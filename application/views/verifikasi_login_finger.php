<style type="text/css">
.verifikasibox{
    margin-top: 20%;
}
.verifikasibox h1{
    margin-bottom: 0;
    font-size: 30px;
    line-height: 1;
    letter-spacing: -1px;
    color:#98bc50;
}
.lds-ripple {
  display: inline-block;
  position: relative;
  width: 100px;
  height: 100px;
}
.lds-ripple div {
  position: absolute;
  border: 4px solid #98bc50;
  opacity: 1;
  border-radius: 50%;
  animation: lds-ripple 1s cubic-bezier(0, 0.2, 0.8, 1) infinite;
}
.lds-ripple div:nth-child(2) {
  animation-delay: -0.5s;
}
@keyframes lds-ripple {
  0% {
    top: 36px;
    left: 36px;
    width: 0;
    height: 0;
    opacity: 1;
}
100% {
    top: 0px;
    left: 0px;
    width: 72px;
    height: 72px;
    opacity: 0;
}
}

</style>
<div class="row-fluid">
    <div class="span12 text-center verifikasibox">
        <div class="lds-ripple"><div></div><div></div></div>
        <h1 class="status"><?php echo $msg?$msg:'';?></h1>
        <?php
        if($verif){
           echo ' <progress value="0" max="10" id="progressBar"></progress>';
        }
        ?>
    </div>
</div>
<script>
    $(document).ready(function(){
        var uri = window.location.toString();
        if (uri.indexOf("?") > 0) {
            var clean_uri = uri.substring(0, uri.indexOf("?"));
            window.history.replaceState({},null, clean_uri);
        }
    });
</script>
<script type="text/javascript">
    <?php
    if($verif){ 
        echo 'var timeleft = 2;
        var downloadTimer = setInterval(function(){
          if(timeleft <= 0){
            clearInterval(downloadTimer);
            window.close();
        }
        document.getElementById("progressBar").value = 10 - timeleft;
        timeleft -= 1;
    }, 1000);';       
}
?>


</script>