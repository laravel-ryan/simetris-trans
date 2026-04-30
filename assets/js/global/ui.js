// 2017 greenery theme animation falling leaves on left bottom
// source: https://codepen.io/MAW/pen/KdmwMb
// implement to simetriss by Nanda
$(document).ready(function() {
/*  var warp = document.getElementById("left-bottom-anim-container");
  if (warp) {
    TweenLite.set("#left-bottom-anim-container",{perspective:500})
    TweenLite.set("#left-bottom-anim-container img",{xPercent:"-50%",yPercent:"-50%"})

    var total = 7;
    var w = warp.getBoundingClientRect().width , h = warp.getBoundingClientRect().height;

    var animm = function (elm){
      TweenMax.to(elm,rndm(6,15),{y:h+100,ease:Linear.easeNone,repeat:-1,delay:-15});
      TweenMax.to(elm,rndm(4,8),{x:'+=100',rotationZ:rndm(0,180),repeat:-1,yoyo:true,ease:Sine.easeInOut});
      TweenMax.to(elm,rndm(2,8),{rotationX:rndm(0,360),rotationY:rndm(0,360),repeat:-1,yoyo:true,ease:Sine.easeInOut,delay:-5});
    };

    var rndm = function (min,max) {
      return min+Math.random()*(max-min)
    };

    for (i=0; i<total; i++){
      var Div = document.createElement('div');
      TweenLite.set(Div,{attr:{class:'leaf'},x:rndm(0,w),y:rndm(-200,-150),z:rndm(-200,200)});
      warp.appendChild(Div);
      animm(Div);
    }
  }*/

  // refreshing animation after idle (no user interaction for some times) by nanda
  var inactivityTime = function () {
    var hutan = ['ayam','kucing','panda','sapi','penguin','gajah','bunglon','monyet','beruang','kelinci','rusa','beruang-selow','parrot','dino','empat-ikan','avocado','mama-sloth','lompat','jerapah','mama-gajah'];
    var hewan = hutan[Math.floor(Math.random() * hutan.length)];
    var t;
    var idletime = 15;
    // DOM Events
    document.onload = resetTimer;
    $(document).on('mousemove mousedown click keypress keydown scroll', function(event) {
      resetTimer();
    });

    $('body').addClass(hewan);

    function imIdle() {
      $('body').addClass('show-idle');
    }

    function resetTimer() {
      clearTimeout(t);
      $('body').removeClass('show-idle');
      t = setTimeout(imIdle, idletime*1000)
    }
  }();

});

