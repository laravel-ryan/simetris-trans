;(function ($, window, document, undefined) {
  $.fn.createCountdown = function (optionvariables) {
    var countdownContainer = this;
    
    var defaults = {
      'canvasId': 'countdownCanvas',
      'canvasClass': 'countdown_canvas',
      'backgroundColor': '#b4e6e5',
      'arcColor': '#e7f7f5',
      'fontStyle': '700',
      'fontFamily': 'Helvetica',
      'startColor': '#124341',
      'endColor': '#972b1f',
      'padding': 20,
      'lineWidth': 12,
      'size': 252,
      'angle': 1.5,
      'countdownValue': 15,
      'endValue': 5,
      'markerWidth': 8,
      'markerHeight': 14
    };
    var options = $.extend({callback: function() {}}, defaults, optionvariables);
    
    var canvas,
        canvasId = options.canvasId,
        canvasClass = options.canvasClass,
        intervalId = canvasId,
        backgroundColor = options.backgroundColor,
        arcColor = options.arcColor,
        font = options.fontStyle + ' ' + (options.size / 2) + 'px ' + options.fontFamily,
        startColor = options.startColor,
        endColor = options.endColor,
        padding = options.padding,
        lineWidth = options.lineWidth,
        width = options.size,
        height = options.size,
        angle = options.angle,
        countdownValue = options.countdownValue,
        endValue = options.endValue,
        markerWidth = options.markerWidth,
        markerHeight = options.markerHeight,
        decreaseStep = 2 / countdownValue,
        x = options.size / 2,
        y = options.size / 2,
        r = options.size / 2,
        radius = r - padding - (lineWidth / 2),
        startAngle = -Math.PI/2,
        endAngle,
        counterClockwise = false,
        runTime = countdownValue,
        startTime,
        currentTime,
        timeDifference;
    
    canvas = document.createElement('canvas');
    canvas.width = width;
    canvas.height = height;
    canvas.setAttribute('id', canvasId);
    canvas.setAttribute('class', canvasClass);
    var context = canvas.getContext('2d');
    
    // Draw countdown
    countdownContainer.drawCountdown = function(angle, color, startColor, value) {
      // Draw circle
      context.beginPath();
      context.arc(x, y, r, 0, 2 * Math.PI, false);
      context.fillStyle = backgroundColor;
      context.fill();
      
      // Draw marker
      if(value > 0) {
        context.beginPath();
        context.moveTo(r, padding);
        context.lineTo(r, padding + (markerHeight * 2));
        context.lineWidth = lineWidth - (markerWidth / 2);
        context.strokeStyle = color;
        context.stroke();
      }
      
      // Draw text
      context.font = font;
      context.textBaseline = 'middle';
      context.textAlign = 'center';
      context.fillStyle = startColor;
      context.fillText(value, x, y);
      
      // Set arc variables
      endAngle = angle * Math.PI;
      
      // Draw arc
      context.beginPath();
      context.arc(x, y, radius, startAngle, endAngle, counterClockwise);
      context.lineWidth = lineWidth;
      context.strokeStyle = color;
      context.stroke();
    };
    
    currentTime = new Date().getTime();
    startTime = currentTime;
    
    // Create interval
    countdownContainer.intervalTrigger = function() {
      return window.setInterval(function() {
        currentTime = new Date().getTime();
        timeDifference = Math.floor((currentTime - startTime) / 1000);
        /*
        // The old version of handling the integers for the countdown value and angle.
        countdownValue -= 1;
        angle -= decreaseStep;
        
        New version uses timestamps to check the time difference between each countdown tick to circumvent the issue with iOS pausing setTimeout/setInterval when a touch event is fired.
        */
        countdownValue = runTime - timeDifference;
        angle = options.angle - (decreaseStep * timeDifference);
        
        if(timeDifference >= runTime) {
          arcColor = endColor;
          startColor = endColor;
          countdownValue = 0;
          angle = -0.5;
        }
        
        if(countdownValue <= endValue) {
          arcColor = endColor;
          startColor = endColor;
        }
        //console.log(countdownValue);
        // add global variable stopCountdown = false to run the countdown
        // to stop countdown before start new instance, set stopCountdown to true
        if (stopCountdown) {
            countdownValue = 0;
        }

        if(countdownValue < 1) {
          window.clearInterval(intervalId);
          if (typeof options.callback == 'function') {
            options.callback.call(this);
          }
        }
        
        context.clearRect(0, 0, width, height);
        countdownContainer.drawCountdown(angle, arcColor, startColor, countdownValue);
      }, 1000);
    };
    
    return countdownContainer.each(function () {
      countdownContainer.html('');
      countdownContainer.append(canvas);
      countdownContainer.drawCountdown(angle, arcColor, startColor, countdownValue);
      intervalId = countdownContainer.intervalTrigger();
    });
  };

  $.fn.createCountdownReservasiInstance = function (optionvariables) {
    var countdownContainer = this;
    
    var defaults = {
      'canvasId': 'countdownCanvas',
      'canvasClass': 'countdown_canvas',
      'backgroundColor': '#b4e6e5',
      'arcColor': '#e7f7f5',
      'fontStyle': '700',
      'fontFamily': 'Helvetica',
      'startColor': '#124341',
      'endColor': '#972b1f',
      'padding': 20,
      'lineWidth': 12,
      'size': 252,
      'angle': 1.5,
      'countdownValue': 15,
      'endValue': 5,
      'markerWidth': 8,
      'markerHeight': 14
    };
    var options = $.extend({callback: function() {}}, defaults, optionvariables);
    
    var canvas,
        canvasId = options.canvasId,
        canvasClass = options.canvasClass,
        intervalId = canvasId,
        backgroundColor = options.backgroundColor,
        arcColor = options.arcColor,
        font = options.fontStyle + ' ' + (options.size / 2) + 'px ' + options.fontFamily,
        startColor = options.startColor,
        endColor = options.endColor,
        padding = options.padding,
        lineWidth = options.lineWidth,
        width = options.size,
        height = options.size,
        angle = options.angle,
        countdownValue = options.countdownValue,
        endValue = options.endValue,
        markerWidth = options.markerWidth,
        markerHeight = options.markerHeight,
        decreaseStep = 2 / countdownValue,
        x = options.size / 2,
        y = options.size / 2,
        r = options.size / 2,
        radius = r - padding - (lineWidth / 2),
        startAngle = -Math.PI/2,
        endAngle,
        counterClockwise = false,
        runTime = countdownValue,
        startTime,
        currentTime,
        timeDifference;
    
    canvas = document.createElement('canvas');
    canvas.width = width;
    canvas.height = height;
    canvas.setAttribute('id', canvasId);
    canvas.setAttribute('class', canvasClass);
    var context = canvas.getContext('2d');
    
    // Draw countdown
    countdownContainer.drawCountdown = function(angle, color, startColor, value) {
      // Draw circle
      context.beginPath();
      context.arc(x, y, r, 0, 2 * Math.PI, false);
      context.fillStyle = backgroundColor;
      context.fill();
      
      // Draw marker
      if(value > 0) {
        context.beginPath();
        context.moveTo(r, padding);
        context.lineTo(r, padding + (markerHeight * 2));
        context.lineWidth = lineWidth - (markerWidth / 2);
        context.strokeStyle = color;
        context.stroke();
      }
      
      // Draw text
      context.font = font;
      context.textBaseline = 'middle';
      context.textAlign = 'center';
      context.fillStyle = startColor;
      context.fillText(value, x, y);
      
      // Set arc variables
      endAngle = angle * Math.PI;
      
      // Draw arc
      context.beginPath();
      context.arc(x, y, radius, startAngle, endAngle, counterClockwise);
      context.lineWidth = lineWidth;
      context.strokeStyle = color;
      context.stroke();
    };
    
    currentTime = new Date().getTime();
    startTime = currentTime;
    
    // Create interval
    countdownContainer.intervalTrigger = function() {
      return window.setInterval(function() {
        currentTime = new Date().getTime();
        timeDifference = Math.floor((currentTime - startTime) / 1000);
        /*
        // The old version of handling the integers for the countdown value and angle.
        countdownValue -= 1;
        angle -= decreaseStep;
        
        New version uses timestamps to check the time difference between each countdown tick to circumvent the issue with iOS pausing setTimeout/setInterval when a touch event is fired.
        */
        countdownValue = runTime - timeDifference;
        angle = options.angle - (decreaseStep * timeDifference);
        
        if(timeDifference >= runTime) {
          arcColor = endColor;
          startColor = endColor;
          countdownValue = 0;
          angle = -0.5;
        }
        
        if(countdownValue <= endValue) {
          arcColor = endColor;
          startColor = endColor;
        }
        //console.log(countdownValue);
        // add global variable stopCountdown = false to run the countdown
        // to stop countdown before start new instance, set stopCountdown to true
        if (stopCountdownReservasi) {
            countdownValue = 0;
        }

        if(countdownValue < 1) {
          window.clearInterval(intervalId);
          if (typeof options.callback == 'function') {
            options.callback.call(this);
          }
        }
        
        context.clearRect(0, 0, width, height);
        countdownContainer.drawCountdown(angle, arcColor, startColor, countdownValue);
      }, 1000);
    };
    
    return countdownContainer.each(function () {
      countdownContainer.html('');
      countdownContainer.append(canvas);
      countdownContainer.drawCountdown(angle, arcColor, startColor, countdownValue);
      intervalId = countdownContainer.intervalTrigger();
    });
  };

  $.fn.createCountdownKemoterapiInstance = function (optionvariables) {
    var countdownContainer = this;
    
    var defaults = {
      'canvasId': 'countdownCanvas',
      'canvasClass': 'countdown_canvas',
      'backgroundColor': '#b4e6e5',
      'arcColor': '#e7f7f5',
      'fontStyle': '700',
      'fontFamily': 'Helvetica',
      'startColor': '#124341',
      'endColor': '#972b1f',
      'padding': 20,
      'lineWidth': 12,
      'size': 252,
      'angle': 1.5,
      'countdownValue': 15,
      'endValue': 5,
      'markerWidth': 8,
      'markerHeight': 14
    };
    var options = $.extend({callback: function() {}}, defaults, optionvariables);
    
    var canvas,
        canvasId = options.canvasId,
        canvasClass = options.canvasClass,
        intervalId = canvasId,
        backgroundColor = options.backgroundColor,
        arcColor = options.arcColor,
        font = options.fontStyle + ' ' + (options.size / 2) + 'px ' + options.fontFamily,
        startColor = options.startColor,
        endColor = options.endColor,
        padding = options.padding,
        lineWidth = options.lineWidth,
        width = options.size,
        height = options.size,
        angle = options.angle,
        countdownValue = options.countdownValue,
        endValue = options.endValue,
        markerWidth = options.markerWidth,
        markerHeight = options.markerHeight,
        decreaseStep = 2 / countdownValue,
        x = options.size / 2,
        y = options.size / 2,
        r = options.size / 2,
        radius = r - padding - (lineWidth / 2),
        startAngle = -Math.PI/2,
        endAngle,
        counterClockwise = false,
        runTime = countdownValue,
        startTime,
        currentTime,
        timeDifference;
    
    canvas = document.createElement('canvas');
    canvas.width = width;
    canvas.height = height;
    canvas.setAttribute('id', canvasId);
    canvas.setAttribute('class', canvasClass);
    var context = canvas.getContext('2d');
    
    // Draw countdown
    countdownContainer.drawCountdown = function(angle, color, startColor, value) {
      // Draw circle
      context.beginPath();
      context.arc(x, y, r, 0, 2 * Math.PI, false);
      context.fillStyle = backgroundColor;
      context.fill();
      
      // Draw marker
      if(value > 0) {
        context.beginPath();
        context.moveTo(r, padding);
        context.lineTo(r, padding + (markerHeight * 2));
        context.lineWidth = lineWidth - (markerWidth / 2);
        context.strokeStyle = color;
        context.stroke();
      }
      
      // Draw text
      context.font = font;
      context.textBaseline = 'middle';
      context.textAlign = 'center';
      context.fillStyle = startColor;
      context.fillText(value, x, y);
      
      // Set arc variables
      endAngle = angle * Math.PI;
      
      // Draw arc
      context.beginPath();
      context.arc(x, y, radius, startAngle, endAngle, counterClockwise);
      context.lineWidth = lineWidth;
      context.strokeStyle = color;
      context.stroke();
    };
    
    currentTime = new Date().getTime();
    startTime = currentTime;
    
    // Create interval
    countdownContainer.intervalTrigger = function() {
      return window.setInterval(function() {
        currentTime = new Date().getTime();
        timeDifference = Math.floor((currentTime - startTime) / 1000);
        /*
        // The old version of handling the integers for the countdown value and angle.
        countdownValue -= 1;
        angle -= decreaseStep;
        
        New version uses timestamps to check the time difference between each countdown tick to circumvent the issue with iOS pausing setTimeout/setInterval when a touch event is fired.
        */
        countdownValue = runTime - timeDifference;
        angle = options.angle - (decreaseStep * timeDifference);
        
        if(timeDifference >= runTime) {
          arcColor = endColor;
          startColor = endColor;
          countdownValue = 0;
          angle = -0.5;
        }
        
        if(countdownValue <= endValue) {
          arcColor = endColor;
          startColor = endColor;
        }
        //console.log(countdownValue);
        // add global variable stopCountdown = false to run the countdown
        // to stop countdown before start new instance, set stopCountdown to true
        if (stopCountdownKemoterapi) {
            countdownValue = 0;
        }

        if(countdownValue < 1) {
          window.clearInterval(intervalId);
          if (typeof options.callback == 'function') {
            options.callback.call(this);
          }
        }
        
        context.clearRect(0, 0, width, height);
        countdownContainer.drawCountdown(angle, arcColor, startColor, countdownValue);
      }, 1000);
    };
    
    return countdownContainer.each(function () {
      countdownContainer.html('');
      countdownContainer.append(canvas);
      countdownContainer.drawCountdown(angle, arcColor, startColor, countdownValue);
      intervalId = countdownContainer.intervalTrigger();
    });
  };


  $.fn.createCountdownOfflineInstance = function (optionvariables) {
    var countdownContainer = this;
    
    var defaults = {
      'canvasId': 'countdownCanvas',
      'canvasClass': 'countdown_canvas',
      'backgroundColor': '#b4e6e5',
      'arcColor': '#e7f7f5',
      'fontStyle': '700',
      'fontFamily': 'Helvetica',
      'startColor': '#124341',
      'endColor': '#972b1f',
      'padding': 20,
      'lineWidth': 12,
      'size': 252,
      'angle': 1.5,
      'countdownValue': 15,
      'endValue': 5,
      'markerWidth': 8,
      'markerHeight': 14
    };
    var options = $.extend({callback: function() {}}, defaults, optionvariables);
    
    var canvas,
        canvasId = options.canvasId,
        canvasClass = options.canvasClass,
        intervalId = canvasId,
        backgroundColor = options.backgroundColor,
        arcColor = options.arcColor,
        font = options.fontStyle + ' ' + (options.size / 2) + 'px ' + options.fontFamily,
        startColor = options.startColor,
        endColor = options.endColor,
        padding = options.padding,
        lineWidth = options.lineWidth,
        width = options.size,
        height = options.size,
        angle = options.angle,
        countdownValue = options.countdownValue,
        endValue = options.endValue,
        markerWidth = options.markerWidth,
        markerHeight = options.markerHeight,
        decreaseStep = 2 / countdownValue,
        x = options.size / 2,
        y = options.size / 2,
        r = options.size / 2,
        radius = r - padding - (lineWidth / 2),
        startAngle = -Math.PI/2,
        endAngle,
        counterClockwise = false,
        runTime = countdownValue,
        startTime,
        currentTime,
        timeDifference;
    
    canvas = document.createElement('canvas');
    canvas.width = width;
    canvas.height = height;
    canvas.setAttribute('id', canvasId);
    canvas.setAttribute('class', canvasClass);
    var context = canvas.getContext('2d');
    
    // Draw countdown
    countdownContainer.drawCountdown = function(angle, color, startColor, value) {
      // Draw circle
      context.beginPath();
      context.arc(x, y, r, 0, 2 * Math.PI, false);
      context.fillStyle = backgroundColor;
      context.fill();
      
      // Draw marker
      if(value > 0) {
        context.beginPath();
        context.moveTo(r, padding);
        context.lineTo(r, padding + (markerHeight * 2));
        context.lineWidth = lineWidth - (markerWidth / 2);
        context.strokeStyle = color;
        context.stroke();
      }
      
      // Draw text
      context.font = font;
      context.textBaseline = 'middle';
      context.textAlign = 'center';
      context.fillStyle = startColor;
      context.fillText(value, x, y);
      
      // Set arc variables
      endAngle = angle * Math.PI;
      
      // Draw arc
      context.beginPath();
      context.arc(x, y, radius, startAngle, endAngle, counterClockwise);
      context.lineWidth = lineWidth;
      context.strokeStyle = color;
      context.stroke();
    };
    
    currentTime = new Date().getTime();
    startTime = currentTime;
    
    // Create interval
    countdownContainer.intervalTrigger = function() {
      return window.setInterval(function() {
        currentTime = new Date().getTime();
        timeDifference = Math.floor((currentTime - startTime) / 1000);
        /*
        // The old version of handling the integers for the countdown value and angle.
        countdownValue -= 1;
        angle -= decreaseStep;
        
        New version uses timestamps to check the time difference between each countdown tick to circumvent the issue with iOS pausing setTimeout/setInterval when a touch event is fired.
        */
        countdownValue = runTime - timeDifference;
        angle = options.angle - (decreaseStep * timeDifference);
        
        if(timeDifference >= runTime) {
          arcColor = endColor;
          startColor = endColor;
          countdownValue = 0;
          angle = -0.5;
        }
        
        if(countdownValue <= endValue) {
          arcColor = endColor;
          startColor = endColor;
        }
        //console.log(countdownValue);
        // add global variable stopCountdown = false to run the countdown
        // to stop countdown before start new instance, set stopCountdown to true
        if (stopCountdownOffline) {
            countdownValue = 0;
        }

        if(countdownValue < 1) {
          window.clearInterval(intervalId);
          if (typeof options.callback == 'function') {
            options.callback.call(this);
          }
        }
        
        context.clearRect(0, 0, width, height);
        countdownContainer.drawCountdown(angle, arcColor, startColor, countdownValue);
      }, 1000);
    };
    
    return countdownContainer.each(function () {
      countdownContainer.html('');
      countdownContainer.append(canvas);
      countdownContainer.drawCountdown(angle, arcColor, startColor, countdownValue);
      intervalId = countdownContainer.intervalTrigger();
    });
  };
}(jQuery, window, document));

// Used to check for canvas support
function isCanvasSupported(){
  var elem = document.createElement('canvas');
  return !!(elem.getContext && elem.getContext('2d'));
}

// Usiage example
// Call the function with different options (no options needed, except and ID and maybe a callback)
// var stopCountdown = false;
// $(window).load(function() {
//   if(isCanvasSupported) {
//     $('.one').createCountdown({
//       canvasId: 'countdownOne',
//       callback: function() {
//         $('<div />', { class: 'message', text: 'Countdown 1 has finished!' }).appendTo($('body'));
//       }
//     });
    
//     $('.two').createCountdown({
//       canvasId: 'countdownTwo',
//       size: 504,
//       padding: 40,
//       lineWidth: 24,
//       countdownValue: 30,
//       endValue: 10,
//       markerWidth: 16,
//       markerHeight: 28,
//       fontStyle: 'bold italic',
//       fontFamily: 'Times New Roman'
//     });
    
//     $('.three').createCountdown({
//       canvasId: 'countdownThree',
//       backgroundColor: '#000000',
//       arcColor: '#333333',
//       startColor: '#333333',
//       endColor: '#fff000',
//       countdownValue: 5,
//       endValue: 2,
//       callback: function() {
//         $('<div />', { class: 'message', text: 'Countdown 3 has finished!' }).appendTo($('body'));
//       }
//     });
//   } else {
//     $('<div />', { class: 'message', text: 'Canvas support needed!' }).appendTo($('body'));
//     $('<div />', { class: 'message', text: 'Run an alternative, (text based perhaps?) counter instead.' }).appendTo($('body'));
//   }
// });
// $('#toggleCountdown').on('click', function(event) {
//   stopCountdown = !stopCountdown;
// });