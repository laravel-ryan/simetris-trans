// NOTICE!! DO NOT USE ANY OF THIS JAVASCRIPT
// IT'S ALL JUST JUNK FOR OUR DOCS!
// ++++++++++++++++++++++++++++++++++++++++++

!function ($) {

  $(function(){

    var $window = $(window)

    // Disable certain links in docs
    $('section [href^=#]').click(function (e) {
      e.preventDefault()
    })

    if ($.affix) {
      // side bar
      setTimeout(function () {
        $('.bs-docs-sidenav').affix({
          offset: {
            top: function () { return $window.width() <= 980 ? 290 : 210 }
          , bottom: 270
          }
        })
      }, 100)
    }

    // make code pretty
    window.prettyPrint && prettyPrint()

    // add-ons
    $('.add-on :checkbox').on('click', function () {
      var $this = $(this)
        , method = $this.attr('checked') ? 'addClass' : 'removeClass'
      $(this).parents('.add-on')[method]('active')
    })

    // add tipsies to grid for scaffolding
    if ($('#gridSystem').length) {
      $('#gridSystem').tooltip({
          selector: '.show-grid > [class*="span"]'
        , title: function () { return $(this).width() + 'px' }
      })
    }
    if ($.tooltip) {
      // tooltip demo
      $('.tooltip-demo').tooltip({
        selector: "a[data-toggle=tooltip]"
      })

      $('.tooltip-test').tooltip()
    }

    if ($.popover) {
      $('.popover-test').popover()

      // popover demo
      $("a[data-toggle=popover]")
        .popover()
        .click(function(e) {
          e.preventDefault()
        })
    }

    // button state demo
    $('#fat-btn')
      .click(function () {
        var btn = $(this)
        btn.button('loading')
        setTimeout(function () {
          btn.button('reset')
        }, 3000)
      })

    // carousel demo
    // $('#myCarousel').carousel()
    // $('#myCarousel2').carousel()

    // javascript build logic
    var inputsComponent = $("#components.download input")
      , inputsPlugin = $("#plugins.download input")
      , inputsVariables = $("#variables.download input")

    // toggle all plugin checkboxes
    $('#components.download .toggle-all').on('click', function (e) {
      e.preventDefault()
      inputsComponent.attr('checked', !inputsComponent.is(':checked'))
    })

    $('#plugins.download .toggle-all').on('click', function (e) {
      e.preventDefault()
      inputsPlugin.attr('checked', !inputsPlugin.is(':checked'))
    })

    $('#variables.download .toggle-all').on('click', function (e) {
      e.preventDefault()
      inputsVariables.val('')
    })

    // request built javascript
    $('.download-btn .btn').on('click', function () {

      var css = $("#components.download input:checked")
            .map(function () { return this.value })
            .toArray()
        , js = $("#plugins.download input:checked")
            .map(function () { return this.value })
            .toArray()
        , vars = {}
        , img = ['glyphicons-halflings.png', 'glyphicons-halflings-white.png']

    $("#variables.download input")
      .each(function () {
        $(this).val() && (vars[ $(this).prev().text() ] = $(this).val())
      })

      $.ajax({
        type: 'POST'
      , url: /\?dev/.test(window.location) ? 'http://localhost:3000' : 'http://bootstrap.herokuapp.com'
      , dataType: 'jsonpi'
      , params: {
          js: js
        , css: css
        , vars: vars
        , img: img
      }
      })
    })
  })

// Modified from the original jsonpi https://github.com/benvinegar/jquery-jsonpi
$.ajaxTransport('jsonpi', function(opts, originalOptions, jqXHR) {
  var url = opts.url;

  return {
    send: function(_, completeCallback) {
      var name = 'jQuery_iframe_' + jQuery.now()
        , iframe, form

      iframe = $('<iframe>')
        .attr('name', name)
        .appendTo('head')

      form = $('<form>')
        .attr('method', opts.type) // GET or POST
        .attr('action', url)
        .attr('target', name)

      $.each(opts.params, function(k, v) {

        $('<input>')
          .attr('type', 'hidden')
          .attr('name', k)
          .attr('value', typeof v == 'string' ? v : JSON.stringify(v))
          .appendTo(form)
      })

      form.appendTo('body').submit()
    }
  }
})


//right post hover
$(function() {
        /**
        * the list of posts
        */
        var list = $('#rp_list ul');
        /**
        * number of related posts
        */
        var elems_cnt = list.children().length;
        
        /**
        * show the first set of posts.
        * 200 is the initial left margin for the list elements
        */
        load(200);
        
        function load(initial){
          list.find('li').hide().andSelf().find('div').css('margin-left',-initial+'px');
          var loaded = 0;
          //show 5 random posts from all the ones in the list. 
          //Make sure not to repeat
          while(loaded < 5){
            var r = Math.floor(Math.random()*elems_cnt);
            var elem = list.find('li:nth-child('+ (r+1) +')');
            if(elem.is(':visible'))
              continue;
            else
              elem.show();
            ++loaded;
          }
          //animate them
          var d = 200;
          list.find('li:visible div').each(function(){
            $(this).stop().animate({
              'marginLeft':'-50px'
            },d += 100);
          });
        }
          
        /**
        * hovering over the list elements makes them slide out
        */  
        list.find('li:visible').on('mouseenter',function () {
          $(this).find('div').stop().animate({
            'marginLeft':'-220px'
          },200);
        }).on('mouseleave',function () {
          $(this).find('div').stop().animate({
            'marginLeft':'-50px'
          },200);
        });
        
        /**
        * when clicking the shuffle button,
        * show 5 random posts
        */
        $('#rp_shuffle').unbind('click')
                .bind('click',shuffle)
                .stop()
                .animate({'margin-left':'-18px'},700);
                
        function shuffle(){
          list.find('li:visible div').stop().animate({
            'marginLeft':'60px'
          },200,function(){
            load(-60);
          });
        }
            });

if (typeof jQuery.validator != 'undefined') {
  jQuery.extend(jQuery.validator.messages, {
      required: "perlu diisi",
      remote: "Please fix this field.",
      email: "Please enter a valid email address.",
      url: "Please enter a valid URL.",
      date: "Please enter a valid date.",
      dateISO: "Please enter a valid date (ISO).",
      number: "Please enter a valid number.",
      digits: "Please enter only digits.",
      creditcard: "Please enter a valid credit card number.",
      equalTo: "Please enter the same value again.",
      accept: "Please enter a value with a valid extension.",
      maxlength: jQuery.validator.format("Please enter no more than {0} characters."),
      minlength: jQuery.validator.format("Please enter at least {0} characters."),
      rangelength: jQuery.validator.format("Please enter a value between {0} and {1} characters long."),
      range: jQuery.validator.format("Please enter a value between {0} and {1}."),
      max: jQuery.validator.format("Please enter a value less than or equal to {0}."),
      min: jQuery.validator.format("Please enter a value greater than or equal to {0}.")
  });
}

// by nanda
String.prototype.padding = function(paddingPlacehold, paddingPos) {
  if(paddingPos == 'right') {
    return String(this + paddingPlacehold).slice(0,paddingPlacehold.length);
  }
  else {
    return String(paddingPlacehold + this).slice(-paddingPlacehold.length);
  };
};

// by nanda
Number.prototype.padding = function(size) {
  var s = String(this);
  while (s.length < (size || 2)) {s = "0" + s;}
  return s;
};

function formatNoRM (norm) {
  var norm = String(norm);
  norm = norm.padding(8);
  return norm.substring(0, 1)+'.'+norm.substring(2, 3)+'.'+norm.substring(4, 5)+'.'+norm.substring(6, 7);
};

function formatNoReg (noreg) {
  var noreg = String(noreg);
  return noreg.substring(0, 1)+'-'+noreg.substring(2, 3)+'-'+noreg.substring(4, 5)+'-'+noreg.substring(6, 17)+'-'+noreg.substring(18, 20);
};

// by nanda
Object.defineProperty(Object.prototype, "toType", {
  enumerable: false,
  writable: true,
  value: function () {
    return ({}).toString.call(this).match(/\s([a-zA-Z]+)/)[1].toLowerCase();
  }
});

}(window.jQuery)

// by nanda
$.fn.changeAlertClass = function(classname) {
  var reg = /^alert-/;
  return $(this).removeClass(function(index, classes) {
    return classes.split(/\s+/).filter(function(c) {
      return reg.test(c);
    }).join(' ');
  })
  .addClass('alert-'+classname);
};

// by nanda
function popupCenter(pageURL, title,w,h) {
  var left = (screen.width/2)-(w/2);
  var top = (screen.height/2)-(h/2);
  var specs = 'toolbar=no, location=no, status=no, menubar=no, resizable=no, scrollbars=yes, copyhistory=no, width='+w+', height='+h+', top='+top+', left='+left;
  var targetWin = window.open(pageURL, title, specs);
}

/**
 * Menghitung nilai indeks massa tubuh (IMT)
 * @param  integer bb berat badan dalam kg
 * @param  integer tb tinggi badan dalam cm
 * @return decimal(2) imt dalam kg/m²
 * @author Nanda Widyatama
 */
function hitungIMT(bb, tb) {
  tb = tb/100;
  return Math.round(bb*100 / Math.pow((tb),2)) / 100;
}

/**
 * Digunakan untuk mendapatkan klasifikasi dari index massa tubuh sesuai http://en.wikipedia.org/wiki/Body_mass_index
 * @param  float  imt  indeks massa tubuh
 * @return string       klasifikasi indeks massa tubuh
 * @author Nanda Widyatama
 */
function getKlasifikasiIMT(imt) {
  klasifikasi = [
    {'batas':16, 'teks':'Sangat Kurus'},
    {'batas':18.5, 'teks':'Kurus'},
    {'batas':25, 'teks':'Ideal'},
    {'batas':30, 'teks':'Gemuk'},
    {'batas':35, 'teks':'Obesitas tk I'},
    {'batas':40, 'teks':'Obesitas tk II'},
    {'batas':200, 'teks':'Obesitas tk III'},
    ];
  klas = 'Tidak terdefinisikan';
  $.each(klasifikasi, function(index, val) {
    if (imt < val['batas']) {
      klas = val['teks'];
      return false;
    }
  });
  return klas;
}
// by nova
// Prevent the backspace key from navigating back.
$(document).unbind('keydown').bind('keydown', function (event) {
    var doPrevent = false;
    if (event.keyCode === 8) {
        var d = event.srcElement || event.target;
        if ((d.tagName.toUpperCase() === 'INPUT' && (d.type.toUpperCase() === 'SEARCH' || d.type.toUpperCase() === 'TEXT' || d.type.toUpperCase() === 'PASSWORD' || d.type.toUpperCase() === 'FILE' || d.type.toUpperCase() === 'NUMBER' || d.type.toUpperCase() === 'DATE' || d.type.toUpperCase() === 'TIME')) 
             || d.tagName.toUpperCase() === 'TEXTAREA' || (d.tagName.toUpperCase() === 'DIV' && d.id == 'editor')) {
            doPrevent = d.readOnly || d.disabled;
        }
        else {
            doPrevent = true;
        }
    }

    if (doPrevent) {
        event.preventDefault();
    }
});

// by nanda to communicate with local/session storage html5
// save to local/session storage
Storage.prototype.setObject = function(key, value) {
  this.setItem(key, JSON.stringify(value));
}
// get from local/session storage
Storage.prototype.getObject = function(key) {
  var value = this.getItem(key);
  return value && JSON.parse(value);
}

// by nanda untuk menampilkan judul modul di title document
$(document).ready(function() {
  var title = $('.blinker').text().replace(/(.*)\((.*)\)/g,'$1').replace(/(.*) - (.*)/g,'$2').trim();
  var oldtitle = document.title;
  if (title.length > 0) {
    document.title = title.replace(/\w\S*/g, function(txt){return txt.charAt(0).toUpperCase() + txt.substr(1).toLowerCase();})+' - '+oldtitle;
  };
  $(document).on('show', '#loading', function(event) {
      $('#loading').parent('.modal-scrollable').addClass('bg-loading');
  });
});


// by nanda fungsi pindah kolom di handsontable
function moveNextCol(table_id, increment) {
  var writeablecell = false;
  var nextcol = increment;
  var sign = increment > 0 ? 1 : -1;
  var $hotInstance = $('#'+table_id).handsontable('getInstance');
  if ($hotInstance.getSettings().readOnly) {
    return {row: 0, col: 1};
  } else {
    while(!writeablecell) {
      if ($hotInstance.getCellMeta(tempPos[0],tempPos[1]+nextcol).readOnly) {
        nextcol = nextcol + increment;
      }
      else {
        writeablecell = true;
      };
    }
    return {row: 0,col: nextcol*sign};
  }
};

// by nanda fungsi pindah kolom di handsontable edisi revisi
function moveNextColumn(table_id, increment, pos) {
  var writeablecell = false;
  var nextcol = increment;
  var sign = increment > 0 ? 1 : -1;
  var $hotInstance = $('#'+table_id).handsontable('getInstance');
  while(!writeablecell && $hotInstance) {
    if ($hotInstance.getCellMeta(pos[0],pos[1]+nextcol).readOnly) {
      nextcol = nextcol + increment;
    }
    else {
      writeablecell = true;
    };
  }
  return {row: 0,col: nextcol*sign};
};

// by nanda handsontable global renderer
function hotGlobalRenderer(instance, td, row, col, prop, value, cellProperties) {
  if (cellProperties.type === 'checkbox') {
    Handsontable.CheckboxCell.renderer.apply(this, arguments);
  }
  else if (cellProperties.type === 'numeric') {
    Handsontable.NumericCell.renderer.apply(this, arguments);
  }
  else if (cellProperties.type === 'autocomplete') {
    Handsontable.AutocompleteCell.renderer.apply(this, arguments);
    td.title = 'Ketik untuk menampilkan pilihan...';
    return true;
  }
  else{
    Handsontable.TextCell.renderer.apply(this, arguments);
  };
  if (cellProperties.placeholder && value === null) {
    td.innerHTML = '<em><small>'+cellProperties.placeholder+'</small></em>';
  };
  // styling center
  if (cellProperties.align) {
    td.style.textAlign = cellProperties.align;
  };
  // styling custom class
  if (cellProperties.class) {
    td.className += ' '+cellProperties.class;
  };
  if (cellProperties.color) {
    td.style.color = cellProperties.color;
  };
  // styling bg color
  var bg_color = instance.getDataAtRowProp(row, 'bg_color');
  if (cellProperties.backgroundColor) {
    td.style.backgroundColor = cellProperties.backgroundColor;
  } else if (bg_color) {
    td.style.backgroundColor = bg_color;
  } else {
    td.style.backgroundColor = '#fff';
  };
  if (cellProperties.icon === 'fontawesome') {
    var $icon = $('<i class="fa"></i>');
    $icon.addClass(value);
    $(td).empty().append($icon);
    $(td).css('cursor','pointer');
    if (typeof cellProperties.class !== 'undefined') {
      $(td).addClass(cellProperties.class);
    }
  };
}

// fungsi untuk mengecek element array exist
// usage: issetArray(arrayname,keydimensi1,keydimensi2,keydimensi3,....);
function issetArray(arr) {
  if (arr === undefined) return false;
  var i, max_i;
  for (i = 1, max_i = arguments.length; i < max_i; i++) {
    arr = arr[arguments[i]];
    if (arr === undefined) return false;
  }
  return true;
}

/*
by nova
semua input dalam div class .virtual-keyboard akan mengaktifkan virtual keyboard
keperluan untuk layar sentuh tanpa keyboard *modul anjungan
*/
if ($.mlKeyboard) {
  $('.virtual-keyboard input').mlKeyboard({layout: 'es'});
}

// by nanda
// fungsi untuk membulatkan hingga 2 digit desimal, ke atas
function evalTwoDigitUp(s_num) {
  var f_num = eval(s_num);
  return Math.ceil((f_num*100).toFixed(1)) / 100;
}

if (typeof setRmSeparatorDom === 'undefined') {
  //  fungsi set separator
  function setRmSeparatorDom($inputObj) {
    var getRm = $inputObj.val();
    if(getRm.indexOf('.') === -1 && getRm.length){
      s1 = getRm.substring(0,2);
      s2 = getRm.substring(2,4);
      s3 = getRm.substring(4,6);
      s4 = getRm.substring(6,8);
      newVal = s1+'.'+s2+'.'+s3+'.'+s4;
      $inputObj.val(newVal);
    };
  }; // end of setRMSeparator
}

if (typeof rmFormaterDom === 'undefined') {
  // fungsi format no rm
  function rmFormaterDom($inputObj) {
    var noRm = $inputObj.val();
    if (noRm) {
      noRm = noRm.replace(/\./g,'');
    };
    $inputObj.val(noRm.padding('00000000','left'));
    setRmSeparatorDom($inputObj);
  }; // end of rmFormatter
}

$.fn.textWidth = function(text, font) {
  if (!$.fn.textWidth.fakeEl) $.fn.textWidth.fakeEl = $('<span>').hide().appendTo(document.body);
  $.fn.textWidth.fakeEl.text(text || this.val() || this.text()).css('font', font || this.css('font'));
  return $.fn.textWidth.fakeEl.width();
};

/**
 * bof Tree (bonsai.js) related javascript function
 * by Nanda Widyatama
 */
$(document).ready(function() {
  $(document).on('click', 'ol.bonsai>li.has-children>strong,ol.bonsai>li.has-children>.branch', function(event) {
    $(this).siblings('div.thumb').trigger('click');
  });
});

/**
 * simple Converter from JSON object to ol>li DOM
 *   used for bonsai.js from json
 *   ex: $('#id').html(simpleJsonToList(json-object)).find('> ol').bonsai()
 * by Nanda Widyatama
 * @param  {object} json json-object
 * @return {html}      html string contains DOM ol>li
 */
function simpleJsonToList (json) {
  if (json) {
    var ol = '<ol>',i,val;
    $.each(json, function(i, val) {
      var key = isNaN(i) ? i : '';
      var attr = '';
      var btn = '';
      var addclass = '';
      if (typeof val === 'object' && val) {
        if (typeof val['id'] !== 'undefined' ) {
          attr += ' data-id="'+val['id']+'"';
          delete val['id'];
        }
        if (typeof val['nomor'] !== 'undefined' ) {
          attr += ' data-nomor="'+val['nomor']+'"';
          delete val['nomor'];
        }
        if (typeof val['tipe'] !== 'undefined' ) {
          attr += ' data-tipe="'+val['tipe']+'"';
          delete val['tipe'];
        }
        if (typeof val['jenis'] !== 'undefined' ) {
          attr += ' data-jenis="'+val['jenis']+'"';
          delete val['jenis'];
        }
        if (typeof val['kat_id'] !== 'undefined' ) {
          attr += ' data-kat-id="'+val['kat_id']+'"';
          delete val['kat_id'];
        }
        if (typeof val['url'] !== 'undefined' ) {
          attr += ' data-url="'+val['url']+'"';
          delete val['url'];
        }
        if (typeof val['status'] !== 'undefined' ) {
          attr += ' data-status="'+val['status']+'"';
          delete val['status'];
        }
        if (typeof val['permission'] !== 'undefined' ) {
          attr += ' data-permission="'+val['permission']+'"';
          delete val['permission'];
        }
        if (typeof val['click'] !== 'undefined') {
          attr += ' data-click="' + val['click'] + '"';
          delete val['click'];
        }
        if (typeof val['title'] !== 'undefined') {
          attr += ' title="' + val['title'] + '"';
          delete val['title'];
        }
        if (typeof val['class'] !== 'undefined') {
          addclass += ' '+ val['class'];
          delete val['class'];
        }
      };
      if (typeof val === 'object' && val !== null && Object.keys(val).length > 0) {
        ol += '<li'+attr+'><span class="branch">'+key+'</span>'+simpleJsonToList(val)+'</li>';
      } else if (typeof val === 'object' && val !== null && Object.keys(val).length === 0 && i !== 'id' && i !== 'kat_id' && i !== 'url' && i !== 'status') {
        ol += '<li class="last-children '+addclass+'" '+attr+'><span class="branch"><span class="bonsai-leaf">'+key+'</span></span></li>';
      } else if (typeof val !== 'undefined' && $.inArray(i, ['id','nomor','tipe','kat_id','url','status']) === -1) {
        if (val == null) val = '';
        key = '<strong>'+key+'</strong>';
        ol += '<li class="last-children '+addclass+'" '+attr+'><span class="branch"><span class="bonsai-leaf">'+key+':&nbsp;'+val+'</span></span></li>';
      }
    });
    ol += '</ol>';
    return ol;
  } else {
    return '';
  }
}

/**
 * Converter from JSON object to ol>li DOM
 *   used for bonsai.js from json to create checkbox/radio tree
 *   ex: $('#id').html(jsonToChecboxList(buildJsonTree(json-object))).find('> ol').bonsai()
 * by Nova Arief Restiaka
 * @param  {object} json json-object
 * @return {html} html string contains DOM ol>li
 */
function jsonToChecboxList (json) {
  var ol = '<ol>',i,val;
  $.each(json, function(i, val) {
    var key = isNaN(i) ? i : '';
    if (typeof val === 'object' && val) {
      var attr = '';
      if (typeof val['value'] !== 'undefined' ) {
        attr += 'data-value="'+val['value']+'"';
      }
      if (typeof val['checked'] !== 'undefined' ) {
        attr += 'data-checked="'+val['checked']+'"';
      }
      if (typeof val['name'] !== 'undefined' ) {
        attr += 'data-name="'+val['name']+'"';
      }
      ol += '<li '+attr+'>'+val['label']+jsonToChecboxList(val['child'])+'</li>';
    }
  });
  ol += '</ol>';
  return ol;
}

/**
 * format JSON object into tree base on index 'parent'
 *   provide structured json for jsonToCheckBoxList() function. (client processing, as alternatif to reduce server processing/php)
 *   ex: $('#id').html(jsonToChecboxList(buildJsonTree(json-object))).find('> ol').bonsai()
 * by Nova Arief Restiaka
 * @param  {object} json json-object each key contain id,name,value,label index
 * @param  {string} parent (uppest level of tree)
 * @return {object} tree json-object each key contain id,name,value,label,child,last_child index
 */
function buildJsonTree(json,parent) {
    var tree = {};
    var x = 0;
    $.each(json, function(i, val) {
      if (typeof val === 'object' && val) {
        if (val['parent'] === parent) {
          var child = buildJsonTree(json,val['id']);
          if (typeof child !== 'undefined') {
            val['child'] = child;
            (child[0] === undefined) ? val['last_child'] = 1 : val['last_child'] = 0;
          } 
          tree[x] = val;
          x++; 
        }
      }
    });
    return tree;
}

// eof Tree (bonsai.js) related javascript function

/**
 * show toast popup message
 * by Nanda Widyatama
 * @dependencies  toastr
 * @param  {string} state success|info|warning|error
 * @param  {string} text  text will be displayed
 * @param  {object} options  additional option parameter
 *   for multiple instance please add 
 *     { 
 *       positionClass: "toast-<position> toast-container", 
 *       containerId: "<id container semmbarang>" 
 *     }
 */
function showToast (state, text, options) {
  toastr[state](text,null,options);
}

/**
 * show loading icon on button bootstrap with fontawesome
 * by Nanda Widyatama
 * @dependencies  jquery, toastr, bootstrap button, fontawesome
 * @param  {string} data_form_id the data-form-id attribute on button
 * @param  {string} state        button progress state: show|hide|success|fail
 * @param  {string} message      message to be shown on toast on success|fail, empty to disable toast
 */
function loadingButton (data_form_id, state, message) {
  var $thebutton = $('.btn[data-form-id='+data_form_id+']');
  if ($thebutton) {
    var $theicon = $thebutton.children('i.fa');
    switch(state) {
      case 'show':
        $thebutton.data('origClasses',$theicon.prop('class'));
        $thebutton.parent('.toolbar').css('opacity', '1');
        $theicon.prop('class','fa fa-spinner fa-spin');
        break;
      case 'hide':
        $thebutton.parent('.toolbar').css('opacity', '');
        $theicon.prop('class',$thebutton.data('origClasses'));
        break;
      case 'success':
        if (message) toastr['success'](message);
        $theicon.prop('class','fa fa-check');
        setTimeout(function() { loadingButton(data_form_id,'hide','') }, 2000);
        break;
      case 'fail':
        if (message) toastr['error'](message);
        $theicon.prop('class','fa fa-frown-o');
        setTimeout(function() { loadingButton(data_form_id,'hide','') }, 3000);
        break;
      default: break;
    }
  };
}

$.fn.serializeObjects = function() {
  var o = {};
  var a = this.serializeArray();
  $.each(a, function() {
    var sub = false;
    if (/\[\]$/.test(this.name)) {
      this.name = this.name.substr(0, this.name.length-2);
      sub = true;
    }
    if (o[this.name] && sub) {
      if (!o[this.name].push) {
        o[this.name] = [o[this.name]];
      }
      o[this.name].push(this.value || '');
    } else {
      o[this.name] = this.value || '';
    }
  });
  return o;
};

/**
 * save individual isian form
 * by Nanda Widyatama
 * @param  {string} form_id id tag form
 * @return {void} 
 */
function ajaxSaveFormIsian (form_id) {
  if ($('#'+form_id)) {
    var data = {};
    var data_isian = $('.'+form_id).serializeObjects();
    if ($('#frm-data-pasien')) {
      var data_pasien = $('#frm-data-pasien').serializeObject();
      $.extend( data_pasien, data_isian);
      data = data_pasien;
    } else {
      data = data_isian;
    }

    
    ajSave = $.ajax({
      url: site_url.replace(/\/*$/, "")+"/general/isian/save_form",
      type: 'POST',
      dataType: 'json',
      data: data,
      beforeSend: function () {
        loadingButton(form_id,'show',null);
        $('.btn[data-form-id='+form_id+']').prop('disabled', true);
      },
    })
    .done(function(res) {
      if (res.status) {
        unsaved = false;
        loadingButton(form_id,'success', res.msg);
        if (typeof callbackSaveFormIsian === 'function') {
          callbackSaveFormIsian(data, res);
        }
      } else {
        loadingButton(form_id,'fail', res.msg);
      }
    })
    .fail(function() {
      loadingButton(form_id,'fail','Terjadi kesalahan saat menyimpan data isian!');
    })
    .always(function() {
      $('.btn[data-form-id='+form_id+']').prop('disabled', false);
    });
  };
}
$(document).on('click', '.btn-save-isian', function(event) {
  event.preventDefault();
  var form_id = $(this).data('formId');
  if (form_id) {
    ajaxSaveFormIsian(form_id);
  };
});

/**
 * Convert number to roman
 * by Nanda Widyatama
 * @param  {integer/string}   num   number
 * @return {string}                 roman number
 */
function numberToRoman(num){
  if (num % 1 != 0) {
    return num; // if any decimal
  }
  num = parseInt(num);
  if (num < 1) { return num; }

  var result = '',
      ref = ['M','CM','D','CD','C','XC','L','XL','X','IX','V','IV','I'],
      xis = [1000,900,500,400,100,90,50,40,10,9,5,4,1];

  if (num >= 4000) {
    num += ''; // need to convert to string for .substring()
    result = '<span style="border-top: 1px solid; margin-top: 2px; display: inline-block; padding-top: 0px;">'+numberToRoman(num.substring(0,num.length-3))+'</span>';
    num = num.substring(num.length-3);
  }

  for (x = 0; x < ref.length; x++){
    while(num >= xis[x]){
      result += ref[x];
      num -= xis[x];
    }
  }
  return result;
}

/**
 * Convert roman to number
 * by Nanda Widyatama
 * @param  {string}   roman   roman number
 * @return {integer}          number
 */
function romanToNumber(roman){
    var s= roman.toUpperCase().replace(/ +/g, ''), 
    L= s.length, sum= 0, i= 0, next, val, 
    R={M: 1000, D: 500, C: 100, L: 50, X: 10, V: 5, I: 1},
    fromBigRoman = function(rn){
      var n= 0, x, n1, S, rx=/(\(*)([MDCLXVI]+)/g;
      while((S= rx.exec(rn))!= null){
        x= S[1].length;
        n1= romanToNumber(S[2]);
        if(isNaN(n1)) return NaN;
        if(x) n1*= Math.pow(1000, x)
        n+= n1;
      }
      return n;
    }
    if (/^[MDCLXVI)(]+$/.test(s)){
      if(s.indexOf('(')== 0) return fromBigRoman(s);
      while(i<L){
        val= R[s.charAt(i++)];
        next= R[s.charAt(i)] || 0;
        if(next-val>0) val*= -1;
        sum+= val;
      }
      if(numberToRoman(sum) === s) return sum;
    }
    return NaN;
}



/**
 * Notification JS
 * Shims up the Notification API
 *
 * @author Andrew Dodson
 * @website http://adodson.com/notification.js/
 */

//
// Does the browser support the the Notification API?
// .. and does it have a permission property?
// Added 27/01/2016 by Nanank

(function(window, document){

  var PERMISSION_GRANTED = 'granted',
    PERMISSION_DENIED = 'denied',
    PERMISSION_UNKNOWN = 'unknown';
  
  var a = [], iv, i=0;

  //
  // Swap the document.title with the notification
  //
  function swaptitle(title){
  
    if(a.length===0){
      a = [document.title];
    }

    a.push(title);

    if(!iv){
      iv = setInterval(function(){

        // has document.title changed externally?
        if(a.indexOf(document.title) === -1 ){
          // update the default title
          a[0] = document.title;
        }
        
        document.title = a[++i%a.length];
      }, 1000);
    }
  }

  function swapTitleCancel(){

    // dont do any more if we haven't got anything open
    if(a.length===0){
      return;
    }
    
    // if an IE overlay is present, kill it
    if("external" in window && "msSiteModeClearIconOverlay" in window.external ){
      window.external.msSiteModeClearIconOverlay();
    }

    clearInterval(iv);
    
    iv = false;
    document.title = a[0];
    a = [];
  }
  
  //
  // Add aevent handlers
  function addEvent(el,name,func){
    if(name.match(" ")){
      var a = name.split(' ');
      for(var i=0;i<a.length;i++){
        addEvent( el, a[i], func);
      }
    }
    if(el.addEventListener){
      el.removeEventListener(name, func, false);
      el.addEventListener(name, func, false);
    }
    else {
      el.detachEvent('on'+name, func);
      el.attachEvent('on'+name, func);
    }
  }


  function check_permission(){
    // Check whether the current desktop supports notifications and if they are authorised,
    // PERMISSION_GRANTED (yes they are supported and permission is granted),
    // PERMISSION_DENIED (yes they are supported, permission has not been granted),
    // -1 (Notifications are not supported)
    
    // IE9
    if(("external" in window) && ("msIsSiteMode" in window.external)){
      return window.external.msIsSiteMode()? PERMISSION_GRANTED : PERMISSION_UNKNOWN;
    }
    else if("webkitNotifications" in window){
      return window.webkitNotifications.checkPermission() === 0 ? PERMISSION_GRANTED : PERMISSION_DENIED;
    }
    else if("mozNotification" in window.navigator){
      return PERMISSION_GRANTED;
    }
    else {
      return PERMISSION_UNKNOWN;
    }
  }

  function update_permission(){
    // Define the current state
    window.Notification.permission = check_permission();
    return window.Notification.permission;
  }


  if(!Object(window.Notification).permission){

    //
    // Bind event handlers to the body
    addEvent(window, "focus scroll click", swapTitleCancel);

    // Assign it.
    window.Notification = function(message, options){

      // ensure this is an instance
      if(!(this instanceof window.Notification)){
        return new window.Notification(message,options);
      }

      var n, self = this;

      //
      options = options || {};

      this.body = options.body || '';
      this.icon = options.icon || '';
      this.lang = options.lang || '';
      this.tag = options.tag || '';
      this.close = function(){

        // remove swapTitle
        swapTitleCancel();

        // Close
        if(Object(n).close){
          n.close();
        }

        self.onclose();
      };
      this.onclick = function(){};
      this.onclose = function(){};

      //
      // Swap document.title
      //
      swaptitle(message);

      //
      // Create Desktop Notifications
      //
      if(("external" in window) && ("msIsSiteMode" in window.external)){
        if(window.external.msIsSiteMode()){
          window.external.msSiteModeActivate();
          if(this.icon){
            window.external.msSiteModeSetIconOverlay(this.icon, message);
          }
        }
      }
      else if("webkitNotifications" in window){
        if(window.webkitNotifications.checkPermission() === 0){
          n = window.webkitNotifications.createNotification(this.icon, message, this.body );
          n.show();
          n.onclick = function(){

            // Fire any user bound events to the onclick function
            self.onclick();

            // redirect the user back to the page
            window.focus();
            setTimeout( function(){ n.cancel(); }, 1000);
          };
        }
      }
      else if( "mozNotification" in window.navigator ){
        var m = window.navigator.mozNotification.createNotification( message, this.body, this.icon );
        m.show();
      }
    };

    window.Notification.requestPermission = function(cb){
      // Setup
      // triggers the authentication to create a notification
      cb = cb || function(){};
  
      // IE9
      if(("external" in window) && ("msIsSiteMode" in window.external)){
        try{
          if( !window.external.msIsSiteMode() ){
            window.external.msAddSiteMode();
            cb( PERMISSION_UNKNOWN );
          }
        }
        catch(e){}
        cb( update_permission() );
      }
      else if("webkitNotifications" in window){
        window.webkitNotifications.requestPermission(function(){
          cb( update_permission() );
        });
      }
      else {
        cb( update_permission() );
      }
    };

    // Get the current permission
    update_permission();
  }
})(window, document);

function desktop_notifications(title,body,timeout)
{
    if( !timeout ){
        timeout = 5000;
    }


    if(Notification.permission !== 'granted' || Notification.permission === 'default' ){
        document.getElementById('js_request_notifications').innerHTML = '<div class="alert alert-danger">Halaman ini membutuhkan permission ke browser untuk menyetujui adanya desktop notifikasi. Silahkan klik "allow" jika ada pemberitahuan di kiri atas browser anda</div>';
        Notification.requestPermission();
    }else{
        document.getElementById('js_request_notifications').innerHTML = '';
    }

    if( notification ){
        notification.close();
    }

    var notification = new Notification( title, {body: body,icon: base_url + "assets/img/logo.png"});
    notification.onshow = function() { 
        setTimeout(function(){
            notification.close();
        },timeout);
    };

    notification.onclick = function(){
        notification.close();
    }

}

function close_desktop_notifications(){
    Notification.close();
}

// Hack to load CSS via javascript
loadCSS = function(href) {
  if ($('link[href="'+href+'"]').length == 0) {

    var cssLink = $("<link>");
    $("head").append(cssLink); //IE hack: append before setting href

    cssLink.attr({
      rel:  "stylesheet",
      type: "text/css",
      href: href
    });
  }
};

function gTerbilang(bilangan) {
  kalimat = "";
  minus = false;
  bilangan = parseInt(bilangan, 10);
  if (bilangan < 0) {
    bilangan = Math.abs(bilangan);
    minus = true;
  }

  bilangan    = String(bilangan);
  var angka   = new Array('0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0');
  var kata    = new Array('','Satu','Dua','Tiga','Empat','Lima','Enam','Tujuh','Delapan','Sembilan');
  var tingkat = new Array('','Ribu','Juta','Milyar','Triliun');

  var panjang_bilangan = bilangan.length;

  /* pengujian panjang bilangan */
  if (panjang_bilangan > 15) {
   kalimat = "Diluar Batas";
   return kalimat;
  }

  /* mengambil angka-angka yang ada dalam bilangan, dimasukkan ke dalam array */
  for (i = 1; i <= panjang_bilangan; i++) {
   angka[i] = bilangan.substr(-(i),1);
  }

  i = 1;
  j = 0;

 
 /* mulai proses iterasi terhadap array angka */
 while (i <= panjang_bilangan) {
 
   subkalimat = "";
   kata1 = "";
   kata2 = "";
   kata3 = "";
 
   /* untuk Ratusan */
   if (angka[i+2] != "0") {
     if (angka[i+2] == "1") {
       kata1 = "Seratus";
     } else {
       kata1 = kata[angka[i+2]] + " Ratus";
     }
   }
 
   /* untuk Puluhan atau Belasan */
   if (angka[i+1] != "0") {
     if (angka[i+1] == "1") {
       if (angka[i] == "0") {
         kata2 = "Sepuluh";
       } else if (angka[i] == "1") {
         kata2 = "Sebelas";
       } else {
         kata2 = kata[angka[i]] + " Belas";
       }
     } else {
       kata2 = kata[angka[i+1]] + " Puluh";
     }
   }
 
   /* untuk Satuan */
   if (angka[i] != "0") {
     if (angka[i+1] != "1") {
       kata3 = kata[angka[i]];
     }
   }
 
   /* pengujian angka apakah tidak nol semua, lalu ditambahkan tingkat */
   if ((angka[i] != "0") || (angka[i+1] != "0") || (angka[i+2] != "0")) {
     subkalimat = kata1+" "+kata2+" "+kata3+" "+tingkat[j]+" ";
   }
 
   /* gabungkan variabe sub kalimat (untuk Satu blok 3 angka) ke variabel kalimat */
   kalimat = subkalimat + kalimat;
   i = i + 3;
   j = j + 1;
 
 }
 
 /* mengganti Satu Ribu jadi Seribu jika diperlukan */
 if ((angka[5] == "0") && (angka[6] == "0")) {
   kalimat = kalimat.replace("Satu Ribu","Seribu");
 }
 if (minus) {
  kalimat = 'Minus ' + kalimat;
 }
 
 return kalimat.trim();
}

function gNumberToCurrency(number, bulat) {
  if (bulat) {
    return number.toFixed().replace(/(\d)(?=(\d{3})+(,|$))/g, '$1,');
  } else {
    return number.toFixed(2).replace(/(\d)(?=(\d{3})+\.)/g, '$1,');
  }
}

function gFormatCurrencyOnTyping($this, event) {
  var selection = window.getSelection().toString();
  if ( selection !== '' ) {
    return;
  }
  if ( $.inArray( event.keyCode, [38,40,37,39] ) !== -1 ) {
    return;
  }
  var input = $this.val();

  var input = input.replace(/[^\.0-9\-.]/g, "");
  input = input ? Math.round(parseFloat( input ) * 100) / 100 : 0;

  $this.val( function() {
    return ( input === 0 ) ? "" : input.toLocaleString( "en-US" );
  });
}

function gFormatStringToDate(string, format) {
  var day = parseInt(string.substr(format.indexOf('dd'),2),10);
  var month = parseInt(string.substr(format.indexOf('MM'),2),10);
  var year = string.substr(format.indexOf('yyyy'),4);
  var hour = format.indexOf('hh') >= 0 ? parseInt(string.substr(format.indexOf('hh'),2),10) : 0;
  var min = format.indexOf('mm') >= 0 ? parseInt(string.substr(format.indexOf('mm'),2),10) : 0;
  var sec = format.indexOf('ss') >= 0 ? parseInt(string.substr(format.indexOf('ss'),2),10) : 0;
  return new Date(year,month-1,day,hour,min,sec);

}

// by nanda untuk menghindari tampilan null pada javascript
if (typeof gIfNull == 'undefined') {
  var gIfNull = function (variable, replacement) {
    if (typeof variable == 'undefined' || !variable || variable == null) {
      variable = replacement;
    }
    return variable;
  };
}

// by nanda untuk extended parsing float
if (typeof gParseFloat == 'undefined') {
  var gParseFloat = function (string) {
    var theFloat = parseFloat(string.replace(/[^\d\.]/g,''));
    return isNaN(theFloat) ? 0 : theFloat;
  };
}

// by nanda untuk mereplace multiple strings
if (typeof gReplaceAll == 'undefined') {
  var gReplaceAll = function (longtext, objReplacer) {
    $.each(objReplacer, function(src, dest) {
      longtext = longtext.replace(new RegExp(src, 'g'), dest);
    });
    return longtext;
  };
}

if (typeof gShowLoading == 'undefined') {
  var gShowLoading = function (params) {
    var loading_text = 'L O A D I N G';
    var element_id;

    if (typeof params === 'string') {
      loading_text = params;
    } else if (typeof params === 'object') {
      if (typeof params.id !== 'undefined') {
        element_id = params.id;
      }
      if (typeof params.message !== 'undefined') {
        loading_text = params.message;
      }
    }
    if (element_id) {
      $('#'+element_id).attr('data-loading-text', loading_text).addClass('show-loading');
    } else {
      $('html').attr('data-loading-text', loading_text).addClass('show-loading');
    }
  };
}

if (typeof gHideLoading == 'undefined') {
  var gHideLoading = function (params) {
    var element_id;

    if (typeof params === 'string') {
      element_id = params;
    } else if (typeof params === 'object') {
      if (typeof params.id !== 'undefined') {
        element_id = params.id;
      }
    }
    if (element_id) {
      $('#'+element_id).attr('data-loading-text','').removeClass('show-loading');
    } else {
      $('html').attr('data-loading-text','').removeClass('show-loading');
    }
  };
}

if (typeof gShowModalLoading == 'undefined') {
  var gShowModalLoading = function (msg) {
    var loading_text = 'L O A D I N G';
    if (msg) {
      $('#loading-notif').html(msg);
    }
    $('#loading').modal('show');
  };
}

if (typeof gHideModalLoading == 'undefined') {
  var gHideModalLoading = function () {
    $('#loading-notif').html('L O A D I N G');
    $('#loading').modal('hide');
  };
}

if (typeof gViewResumeEMR == 'undefined') {
  var gViewResumeEMR = function (pasien, params, callback) {
    if (typeof pasien === 'object') {
      $.ajax({
        url: site_url.replace(/\/*$/, "") + '/emr/form/resume/bs2',
        type: 'POST',
        dataType: 'html',
        data: {
          pasien: pasien,
          params: params
        },
        beforeSend: function () {
          gShowLoading({
            id: 'containerResumeEMR',
            message: 'Loading Resume',
          })
          $('#containerResumeEMR').html('');
        }
      }).done(function (res) {
        $('#containerResumeEMR').html(res);
      }).fail(function (jqXHR, textStatus, errorThrown) {
        if (jqXHR.aborted) {
          showToast('error', 'Terjadi error saat mengambil resume emr');
        }
      }).always(function () {
        if (typeof callback === 'function') {
          callback();
        }
        gHideLoading({id: 'containerResumeEMR'})
      });
    }
  }
}

if (typeof gViewSingleResumeEMR == 'undefined') {
  var gViewSingleResumeEMR = function (pasien, params, callback) {
    if (typeof pasien === 'object') {
      $.ajax({
        url: site_url.replace(/\/*$/, "") + '/emr/form/resume/single_reg_html',
        type: 'POST',
        dataType: 'html',
        data: {
          pasien: pasien,
          params: params
        },
        beforeSend: function () {
          $('#containerResumeEMR').html('');
        }
      }).done(function (res) {
        $('#containerResumeEMR').html(res);
      }).fail(function (jqXHR, textStatus, errorThrown) {
        if (jqXHR.aborted) {
          showToast('error', 'Terjadi error saat mengambil resume emr');
        }
      }).always(function () {
        if (typeof callback === 'function') {
          callback();
        } 
      });
    }
  }
}
if (typeof nl2br == 'undefined') {
  function nl2br (str) {
    if (typeof str === 'undefined' || str === null) {
      return '';
    }
    var breakTag = '<br>';
    return (str + '').replace(/([^>\r\n]?)(\r\n|\n\r|\r|\n)/g, '$1' + breakTag + '$2');
  }
}
$(document).ready(function() {
  $(document).on('click', '.alert button.close', function(event) {
    event.preventDefault();
    $(this).closest('.alert').fadeOut('500');
  });
});

String.prototype.trimLeft = function(charlist) {
  if (charlist === undefined)
    charlist = "( |\n)";
  return this.replace(new RegExp("^[" + charlist + "]+"), "");
};

String.prototype.trimRight = function(charlist) {
  if (charlist === undefined)
    charlist = "( |\n)";
  return this.replace(new RegExp("[" + charlist + "]+$"), "");
};
/* USAGE 
  var string = "he loves she";
  console.debug(string.trim("hes "));
  // prints "lov"

  SOURCE: https://www.sitepoint.com/trimming-strings-in-javascript/
*/
String.prototype.builtInTrim = String.prototype.trim;
String.prototype.trim = function(charlist) {
  if (charlist === undefined) {
    return this.builtInTrim()
  } else {
    return this.trimLeft(charlist).trimRight(charlist);
  }
};


// by nanda untuk memecah array menjadi beberapa bagian
// Usage [].chunk(jumlah_isi_setiap_elemen_baru)
Object.defineProperty(Array.prototype, 'chunk', {
  value: function(chunkSize) {
    var R = [];
    for (var i = 0; i < this.length; i += chunkSize)
      R.push(this.slice(i, i + chunkSize));
    return R;
  }
});

// by nanda to create url friendly string
function slugify(str) {
  str = str.replace(/^\s+|\s+$/g, ''); // trim leading/trailing white space
  str = str.toLowerCase(); // convert string to lowercase
  str = str.replace(/[^a-z0-9 -]/g, '') // remove any non-alphanumeric characters
           .replace(/\s+/g, '-') // replace spaces with hyphens
           .replace(/-+/g, '-'); // remove consecutive hyphens
  return str;
}


if (typeof number_format == 'undefined') {
  function number_format(number, decimals, dec_point, thousands_sep) {
    number = (number + '').replace(/[^0-9+\-Ee.]/g, '');
    var n = !isFinite(+number) ? 0 : +number, 
      prec = !isFinite(+decimals) ? 0 : Math.abs(decimals),
      sep = (typeof thousands_sep === 'undefined') ? ',' : thousands_sep,
      dec = (typeof dec_point === 'undefined') ? '.' : dec_point,
      toFixedFix = function (n, prec) {
        // Fix for IE parseFloat(0.55).toFixed(0) = 0;
        var k = Math.pow(10, prec);
        return Math.round(n * k) / k;
      },
      s = (prec ? toFixedFix(n, prec) : Math.round(n)).toString().split('.');
    if (s[0].length > 3) {
      s[0] = s[0].replace(/\B(?=(?:\d{3})+(?!\d))/g, sep);
    }
    if ((s[1] || '').length < prec) {
      s[1] = s[1] || '';
      s[1] += new Array(prec - s[1].length + 1).join('0');
    }
    return s.join(dec);
  }
}

if (typeof gFormatDecimalHTML == 'undefined') {
  function gFormatDecimalHTML(number, decimalWrapper, lang) {
    if (typeof decimalWrapper == 'undefined') {
      decimalWrapper = '<span class="str-decimal smaller lighter">#</span>';
    }
    var number_l = Math.floor(number);
    if (lang == 'EN') {
      tho_separator = ',';
      dec_separator = '.';
    } else {
      tho_separator = '.';
      dec_separator = ',';
    }
    var number_r = dec_separator + (''+(Math.floor((Math.round((number - number_l) * 100) > 0)) ? Math.floor(Math.round((number - number_l) * 100)) : '00')).padding('00');
    decimalWrapper = gReplaceAll(decimalWrapper, {'#': number_r})
    return number_format(number_l,0,'',tho_separator) + decimalWrapper;
  }
}

if (typeof gNamaBulan == 'undefined') {
  function gNamaBulan(index) { // start from 1:Januari
    var bulan = {
      1: 'Januari',
      2: 'Februari',
      3: 'Maret',
      4: 'April',
      5: 'Mei',
      6: 'Juni',
      7: 'Juli',
      8: 'Agustus',
      9: 'September',
      10: 'Oktober',
      11: 'November',
      12: 'Desember',
    }
    return typeof bulan[index] != 'undefined' ? bulan[index] : 'Invalid'
  }
}

if (typeof gHitungUmur == 'undefined') {
  /*
   * return (string) umur sesuai format
   * (string) tgl
   * (string) format_tgl dalam mommentjs format
   * (string) format_output {{t}}: tahun, {{b}}: bulan, {{h}} hari
   * by nanda
   */
  function gHitungUmur(tgl, format_tgl='DD/MM/YYYY', format_umur='{{t}} th {{b}} bl {{h}} hr') { 
    let born = moment(tgl, format_tgl)
    let now = moment()
    let umur_thn = now.diff(born, 'year')
    born.add(umur_thn, 'years')
    let umur_bln = now.diff(born, 'months')
    born.add(umur_bln, 'months')
    let umur_hari = now.diff(born, 'days')
    return gReplaceAll(format_umur,{
      '{{t}}': umur_thn,
      '{{b}}': umur_bln,
      '{{h}}': umur_hari,
    })
  }
}

if (typeof exportExcel == 'undefined') {
  function exportExcel(elem, content_id, filename) {
    var table = document.getElementById(content_id);
    var html = table.outerHTML;
    var url = 'data:application/vnd.ms-excel,' + escape(html); // Set your html table into url 
    elem.setAttribute("href", url);
    elem.setAttribute("download", filename+".xls"); // Choose the file name
    return false;
  }
}